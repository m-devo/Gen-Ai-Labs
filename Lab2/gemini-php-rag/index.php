<?php
require 'vendor/autoload.php';
use Smalot\PdfParser\Parser;

$apiKey = ""; 
$answer = "";

function cosineSimilarity($a, $b) {
    $dot = 0; $magA = 0; $magB = 0;
    for($i=0; $i<count($a); $i++){
        $dot += $a[$i]*$b[$i];
        $magA += $a[$i]*$a[$i];
        $magB += $b[$i]*$b[$i];
    }
    return $dot / (sqrt($magA)*sqrt($magB));
}

function getEmbeddings($texts, $apiKey) {
    $texts = array_map(fn($t) => mb_convert_encoding($t, 'UTF-8', 'UTF-8'), $texts);
    $ch = curl_init("https://api.openai.com/v1/embeddings");
    $data = [
        "model" => "text-embedding-3-small",
        "input" => $texts
    ];
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Authorization: Bearer $apiKey"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    $response = curl_exec($ch);
    curl_close($ch);
    $result = json_decode($response, true);
    if(!isset($result['data'])) {
        throw new Exception("Embeddings Error: " . ($result['error']['message'] ?? $response));
    }
    return array_map(fn($item) => $item['embedding'], $result['data']);
}

if(isset($_POST['question']) && !empty($_POST['question'])) {
    $question = $_POST['question'];
    try {
        $parser = new Parser();
        $pdf = $parser->parseFile('Mohamed-Ahmed.pdf');
        $text = $pdf->getText();

        function splitText($text, $chunkSize = 1000, $overlap = 100) {
            $chunks = [];
            $start = 0;
            $len = strlen($text);
            while ($start < $len) {
                $chunks[] = substr($text, $start, $chunkSize);
                $start += ($chunkSize - $overlap);
            }
            return $chunks;
        }

        $chunks = splitText($text);
        $chunkEmbeddings = getEmbeddings($chunks, $apiKey);
        $queryEmbedding = getEmbeddings([$question], $apiKey)[0];

        $similarities = [];
        foreach($chunkEmbeddings as $idx => $emb) {
            $similarities[] = [
                'chunk' => $chunks[$idx],
                'similarity' => cosineSimilarity($queryEmbedding, $emb)
            ];
        }
        usort($similarities, fn($a,$b) => $b['similarity'] <=> $a['similarity']);
        $topChunks = array_map(fn($item) => $item['chunk'], array_slice($similarities, 0, 3));
        $context = implode("\n\n", $topChunks);

        $prompt = "Context:\n$context\n\nQuestion: $question\nAnswer:";

        $ch = curl_init("https://api.openai.com/v1/chat/completions");
        $data = [
            "model" => "gpt-4o-mini",
            "messages" => [["role" => "user", "content" => $prompt]],
            "temperature" => 0.3
        ];
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer $apiKey"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $response = curl_exec($ch);
        curl_close($ch);
        $result = json_decode($response, true);
        $answer = $result['choices'][0]['message']['content'] ?? "Error in Chat API";
    } catch(Exception $e) {
        $answer = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP RAG System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-10">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-xl font-bold mb-4"> RAG</h1>
        <form method="POST">
            <input type="text" name="question" class="w-full border p-2 mb-4" placeholder="Ask something...">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Ask</button>
        </form>
        <?php if($answer): ?>
            <div class="mt-6 p-4 bg-gray-50 border-l-4 border-blue-500">
                <p class="whitespace-pre-wrap"><?php echo htmlspecialchars($answer); ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
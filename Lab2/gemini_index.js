    import fs from "fs"
    import * as pdfjsLib from "pdfjs-dist/legacy/build/pdf.mjs"
    import { RecursiveCharacterTextSplitter } from "@langchain/textsplitters"
    import { GoogleGenerativeAIEmbeddings, ChatGoogleGenerativeAI } from "@langchain/google-genai"

    const apiKey = ""

    function cosineSimilarity(a, b) {
        const dotProduct = a.reduce((sum, val, i) => sum + val * b[i], 0);
        const magnitudeA = Math.sqrt(a.reduce((sum, val) => sum + val * val, 0));
        const magnitudeB = Math.sqrt(b.reduce((sum, val) => sum + val * val, 0));
        return dotProduct / (magnitudeA * magnitudeB);
    }

    const runRag =  async function(question) {

        const pdfBuffer = fs.readFileSync("./Mohamed-Ahmed.pdf");
        const uint8Array = new Uint8Array(pdfBuffer);
        const pdf = await pdfjsLib.getDocument({ data: uint8Array }).promise;

        let text = "";
        for (let i = 1; i <= pdf.numPages; i++) {
            const page = await pdf.getPage(i);
            const content = await page.getTextContent();
            text += content.items.map((item) => item.str).join(" ") + "\n";
        }

        const textSplitter = new RecursiveCharacterTextSplitter({
            chunkSize: 500,
            chunkOverlap: 50
        });

        const chunks = await textSplitter.splitText(text);

        const embeddings = new GoogleGenerativeAIEmbeddings({
            apiKey,
            model: "text-embedding-004"
        });

        const chunkEmbeddings = await embeddings.embedDocuments(chunks);

        const queryEmbedding = await embeddings.embedQuery(question);

        const similarities = chunkEmbeddings.map((embedding, idx) => ({
            chunk: chunks[idx],
            similarity: cosineSimilarity(queryEmbedding, embedding)
        }));

        similarities.sort((a, b) => b.similarity - a.similarity);

        const topChunks = similarities.slice(0, 3).map(s => s.chunk);
        const context = topChunks.join("\n\n");

        const prompt = `Based on the following context, answer the question.

        Context:
        ${context}

        Question: ${question}

        Answer:`;

        const model = new ChatGoogleGenerativeAI({
            apiKey,
            model: "gemini-2.5-flash",
            temperature: 0.7,
            maxOutputTokens: 1024
        });

        const response = await model.invoke(prompt);

        return response.content;
    }

    if (process.argv[1].includes("gemini_index.js")) {
    const question = process.argv[2] || "What are the skills Mohamed Have?";
    runRag(question)
        .then(answer => {
            console.log("\nQuestion:", question);
            console.log("Answer:", answer);
        })
        .catch(console.error);
    }

    export default runRag;
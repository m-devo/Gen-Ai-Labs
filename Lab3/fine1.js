import fs from "fs";
import { HfInference } from "@huggingface/inference";
import mammoth from "mammoth";
import "dotenv/config"

const hf = new HfInference(process.env.HF_TOKEN);

async function askBot(questions, filePath) {
    let knowledge = "";
    try {
        const result = await mammoth.extractRawText({ path: filePath });
        knowledge = result.value;
    } catch (err) { return console.error("File Load Error:", err.message); }

    console.log("Starting Fine-tuning Simulation (Few-Shot)...");

    for (const question of questions) {
        try {
            const response = await hf.chatCompletion({
                model: "Qwen/Qwen2.5-7B-Instruct",
                messages: [
                    { 
                        role: "system", 
                        content: `أنت مساعد قانوني ذكي تم ضبطك للعمل على القرارات الوزارية الإماراتية.
                        سأعطيك أمثلة لكيفية معالجة النصوص القانونية بصرامة:` 
                    },
                    { role: "user", content: "هل القرار يخص قانون العقوبات العام؟" },
                    { role: "assistant", content: "الإجابة: لا، هذا القرار إداري تنظيمي يخص الشركات المساهمة فقط ولا علاقة له بقانون العقوبات العام." },
                    
                    { role: "user", content: "ما هي الدولة المعنية بهذا النص؟" },
                    { role: "assistant", content: "الإجابة: بناءً على مرجعيات النص، الدولة المعنية هي دولة الإمارات العربية المتحدة." },
                    
                    { role: "user", content: " هل يوجد ذكر لمصر في هذا القرار؟" },
                    { role: "assistant", content: "الإجابة: غير موجود. القرار يقتصر على الشركات الخاضعة للقانون الإماراتي." },

                    { 
                        role: "user", 
                        content: `النص المرجعي الحقيقي:\n${knowledge}\n\nالسؤال المطلوب الإجابة عليه الآن: ${question}` 
                    }
                ],
                max_tokens: 500,
                temperature: 0.7, 
                top_p: 0.1       
            });

            const answer = response.choices[0].message.content;

            console.log(`\n Question: ${question}`);
            console.log(`Answer: ${answer.trim()}`);
            console.log("--------------------------------------");

        } catch (error) {
            console.error(`SDK Error: ${error.message}`);
        }
    }
}

const myQuestions = [
    "ما هو موضوع القرار ؟",
    "هل القرار يتحدث عن حقوق الطفل في مصر؟",
    "ما هي عقوبة مخالفة المادة العاشرة؟"
];

askBot(myQuestions, "./Resolution-No.2-297.docx");
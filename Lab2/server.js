import express from "express";
import runRAG  from "./gemini_index.js"; 

const app = express();
app.use(express.json());

app.get("/", (req, res) => {
    res.send("Hello from RAG API!");
});

app.get("/ask", async (req, res) => {
    try {
        const question = req.query.q || "What is AI?"; 
        const answer = await runRAG(question);
        res.json({ question, answer });
    } catch (error) {
        console.log(error);
        res.status(500).send("Error generating answer");
    }
});

const port = 3000;
app.listen(port, () => {
    console.log(`Server running on http://localhost:${port}`);
});
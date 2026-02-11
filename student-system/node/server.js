const express = require("express");
const fetch = require("node-fetch");
const app = express();

const PORT = 3001;

// Simple API endpoint
app.get("/api/students", async (req, res) => {
    try {
        const response = await fetch(
            "http://localhost/student-system/backend/read_students.php"
        );
        const data = await response.json();
        res.json(data);
    } catch (error) {
        res.status(500).json({ error: "Failed to fetch students" });
    }
});

app.listen(PORT, () => {
    console.log(`Node server running on http://localhost:${PORT}`);
});

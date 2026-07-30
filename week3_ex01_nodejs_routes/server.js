const express = require("express");

const app = express();
const port = 3000;

app.use(express.json());

app.get("/products", (req, res) => {
  res.json({ message: "This is the GET products route" });
});

app.post("/products", (req, res) => {
  res.json({ message: "This is the POST products route, a new product was added" });
});

app.put("/products", (req, res) => {
  res.json({ message: "This is the PUT products route, a product was fully updated" });
});

app.patch("/products", (req, res) => {
  res.json({ message: "This is the PATCH products route, a product was partially updated" });
});

app.delete("/products", (req, res) => {
  res.json({ message: "This is the DELETE products route, a product was removed" });
});

app.get("/employees", (req, res) => {
  res.json({ message: "This is the GET employees route" });
});

app.post("/employees", (req, res) => {
  res.json({ message: "This is the POST employees route, a new employee was added" });
});

app.put("/employees", (req, res) => {
  res.json({ message: "This is the PUT employees route, an employee was fully updated" });
});

app.patch("/employees", (req, res) => {
  res.json({ message: "This is the PATCH employees route, an employee was partially updated" });
});

app.delete("/employees", (req, res) => {
  res.json({ message: "This is the DELETE employees route, an employee was removed" });
});

app.get("/health", (req, res) => {
  res.json({ status: "ok", timestamp: new Date().toISOString() });
});

app.listen(port, () => {
  console.log(`TechVibe API is running at http://localhost:${port}`);
});

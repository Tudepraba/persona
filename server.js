const express = require("express");
const path = require("path");
const cv = require("./data/cv.json");

const app = express();
const PORT = process.env.PORT || 3000;

// Menampilkan website portofolio
app.use(express.static(__dirname));

// Endpoint GET API untuk mengambil data CV
app.get("/api/cv", (req, res) => {
  res.status(200).json({
    status: "success",
    message: "Data CV berhasil diambil",
    data: cv
  });
});

// Endpoint untuk mengecek apakah server aktif
app.get("/api/health", (req, res) => {
  res.status(200).json({
    status: "success",
    message: "Server API aktif"
  });
});

app.listen(PORT, () => {
  console.log(`Website: http://localhost:${PORT}`);
  console.log(`GET API CV: http://localhost:${PORT}/api/cv`);
});

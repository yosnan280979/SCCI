const express = require("express");
const app = express();
const routes = require("./routes"); // ?? importa tu index.js de rutas

// Middlewares globales
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Prefijo /api para todas las rutas
app.use("/api", routes);

// Manejo de errores básicos
app.use((req, res) => {
  res.status(404).json({ error: "Ruta no encontrada" });
});

module.exports = app;

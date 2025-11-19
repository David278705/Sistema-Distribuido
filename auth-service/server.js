const express = require("express");
const mongoose = require("mongoose");
const cors = require("cors");
const bodyParser = require("body-parser");
require("dotenv").config();

const authRoutes = require("./routes/auth");

const app = express();
const PORT = process.env.PORT || 3000;

// Middleware
app.use(cors());
app.use(bodyParser.json());
app.use(bodyParser.urlencoded({ extended: true }));

// Logging middleware
app.use((req, res, next) => {
    console.log(`[${new Date().toISOString()}] ${req.method} ${req.path}`);
    next();
});

// Rutas
app.use("/api/auth", authRoutes);

// Ruta de health check
app.get("/health", (req, res) => {
    res.json({
        status: "ok",
        service: "auth-service",
        timestamp: new Date().toISOString(),
        database:
            mongoose.connection.readyState === 1 ? "connected" : "disconnected",
    });
});

// Conectar a MongoDB
mongoose
    .connect(process.env.MONGODB_URI, {
        useNewUrlParser: true,
        useUnifiedTopology: true,
    })
    .then(() => {
        console.log("✓ Conectado a MongoDB Auth");
        // Iniciar servidor solo después de conectar a la BD
        app.listen(PORT, "0.0.0.0", () => {
            console.log(
                `✓ Servidor de autenticación corriendo en puerto ${PORT}`
            );
        });
    })
    .catch((error) => {
        console.error("✗ Error al conectar a MongoDB:", error);
        process.exit(1);
    });

// Manejo de errores
app.use((err, req, res, next) => {
    console.error("Error:", err);
    res.status(500).json({
        success: false,
        message: "Error interno del servidor",
        error: process.env.NODE_ENV === "development" ? err.message : undefined,
    });
});

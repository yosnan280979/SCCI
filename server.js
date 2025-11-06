require("dotenv").config();
const app = require("./src/app");
const sequelize = require("./src/config/database"); // ?? aquí debe exportarse un Sequelize válido

const PORT = process.env.PORT || 5000;

(async () => {
  try {
    await sequelize.authenticate();
    console.log("? DB connected");
    app.listen(PORT, () => console.log(`?? Backend on http://scci.imeco.cu:${PORT}`));
  } catch (err) {
    console.error("? DB connection error:", err.message);
    process.exit(1);
  }
})();

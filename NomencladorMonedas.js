module.exports = (sequelize, DataTypes) => {
  const NomencladorMonedas = sequelize.define("NomencladorMonedas", {
    IdMoneda: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Moneda" },
    Moneda: { type: DataTypes.STRING(50), field: "Moneda" }
  }, {
    tableName: "Nomenclador Monedas",
    timestamps: false
  });

  return NomencladorMonedas;
};

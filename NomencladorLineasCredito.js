module.exports = (sequelize, DataTypes) => {
  const NomencladorLineasCredito = sequelize.define("NomencladorLineasCredito", {
    IdLineacredito: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Lineacredito" },
    LineaCredito: { type: DataTypes.STRING(50), field: "Linea de Crédito" }
  }, {
    tableName: "Nomenclador Lineas Credito",
    timestamps: false
  });

  return NomencladorLineasCredito;
};

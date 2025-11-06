module.exports = (sequelize, DataTypes) => {
  const NomencladorFuentesFinan = sequelize.define("NomencladorFuentesFinan", {
    IdFuentefinan: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Fuentefinan" },
    FuenteFinanciamiento: { type: DataTypes.STRING(50), field: "Fuente Financiamiento" }
  }, {
    tableName: "Nomenclador Fuentes Financiamiento",
    timestamps: false
  });

  return NomencladorFuentesFinan;
};

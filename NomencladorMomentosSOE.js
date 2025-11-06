module.exports = (sequelize, DataTypes) => {
  const NomencladorMomentosSOE = sequelize.define("NomencladorMomentosSOE", {
    IdMomentoSOE: { type: DataTypes.INTEGER, primaryKey: true, field: "Id MomentoSOE" },
    MomentoSOE: { type: DataTypes.STRING(50), field: "Momento SOE" }
  }, {
    tableName: "Nomenclador de Momentos SOE",
    timestamps: false
  });

  return NomencladorMomentosSOE;
};

module.exports = (sequelize, DataTypes) => {
  const Pais = sequelize.define("Pais", {
    IdPais: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Pais" },
    Nombre: { type: DataTypes.STRING(255), allowNull: false, field: "Pais" }
  }, {
    tableName: "Nomenclador Paises",
    timestamps: false
  });

  Pais.associate = (models) => {
    Pais.hasMany(models.Proveedor, { foreignKey: "pais_id" });
  };

  return Pais;
};

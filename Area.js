// src/models/Area.js
module.exports = (sequelize, DataTypes) => {
  const Area = sequelize.define("Area", {
    IdArea: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Area" },
    Area: { type: DataTypes.STRING(50) }
  }, {
    tableName: "Nomenclador Areas",
    timestamps: false
  });

  Area.associate = (models) => {
    Area.hasMany(models.Usuario, { foreignKey: "Id Area" });
  };

  return Area;
};

module.exports = (sequelize, DataTypes) => {
  const TipoUsuario = sequelize.define("TipoUsuario", {
    IdTipoUsuario: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Tipo Usuario" },
    TipoUsuario: { type: DataTypes.STRING(50), field: "Tipo Usuario" }
  }, {
    tableName: "Nomenclador Tipos Usuarios",
    timestamps: false
  });

  TipoUsuario.associate = (models) => {
    TipoUsuario.hasMany(models.Usuario, { foreignKey: "Id Tipo Usuario" });
  };

  return TipoUsuario;
};

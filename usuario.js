module.exports = (sequelize, DataTypes) => {
  const Usuario = sequelize.define("Usuario", {
    Usuario: { type: DataTypes.STRING(50), primaryKey: true, allowNull: false, unique: true },
    PWD: { type: DataTypes.STRING(255), allowNull: false },
    IdTipoUsuario: { type: DataTypes.INTEGER, field: "Id Tipo Usuario" },
    IdArea: { type: DataTypes.INTEGER, field: "Id Area" },
    IdEspecialista: { type: DataTypes.INTEGER, field: "Id Especialista" },
    NombreCompleto: { type: DataTypes.STRING(255), field: "Nombre Completo" }
  }, {
    tableName: "Nomenclador Usuarios",
    timestamps: false
  });

  Usuario.associate = (models) => {
    Usuario.belongsTo(models.Area, { foreignKey: "Id Area" });
    Usuario.belongsTo(models.TipoUsuario, { foreignKey: "Id Tipo Usuario" });
  };

  return Usuario;
};

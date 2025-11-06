import mariadb from 'mariadb';
import dotenv from 'dotenv';

dotenv.config();

// Crear un pool de conexiones
const pool = mariadb.createPool({
  host: process.env.DB_HOST,
  port: process.env.DB_PORT,
  user: process.env.DB_USER,
  password: process.env.DB_PASS,
  database: process.env.DB_NAME || 'scci',
  connectionLimit: 10,
  acquireTimeout: 60000,
  reconnect: true,
});

export default pool;
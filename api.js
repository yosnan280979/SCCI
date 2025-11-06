import axios from 'axios';

const API_BASE_URL = 'http://scci.imeco.cu:5000/api';

const api = axios.create({
  baseURL: API_BASE_URL,
  timeout: 30000,
  headers: {
    'Content-Type': 'application/json',
  }
});

// Interceptor para requests
api.interceptors.request.use(
  (config) => {
    const timestamp = new Date().toLocaleTimeString();
    console.log(`?? [${timestamp}] Realizando request: ${config.method?.toUpperCase()} ${config.url}`);
    return config;
  },
  (error) => {
    console.error('? Error en request:', error);
    return Promise.reject(error);
  }
);

// Interceptor para responses
api.interceptors.response.use(
  (response) => {
    const timestamp = new Date().toLocaleTimeString();
    console.log(`? [${timestamp}] Response recibido: ${response.status} ${response.config.url}`);
    return response;
  },
  (error) => {
    const timestamp = new Date().toLocaleTimeString();
    console.error(`? [${timestamp}] Error en API:`, {
      url: error.config?.url,
      method: error.config?.method,
      status: error.response?.status,
      message: error.response?.data?.message || error.message
    });
    
    // Manejo específico de errores
    if (error.response?.status === 404) {
      console.error('?? Recurso no encontrado');
    } else if (error.response?.status === 500) {
      console.error('?? Error interno del servidor');
    } else if (error.code === 'ECONNABORTED') {
      console.error('? Timeout de la solicitud');
    } else if (error.code === 'NETWORK_ERROR') {
      console.error('?? Error de conexión de red');
    }
    
    return Promise.reject(error);
  }
);

export default api;
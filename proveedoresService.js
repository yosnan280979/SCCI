import api from './api';

export const proveedoresService = {
  getAll: async () => {
    const response = await api.get('/proveedores');
    return response.data;
  },

  create: async (proveedorData) => {
    const response = await api.post('/proveedores', proveedorData);
    return response.data;
  }
};
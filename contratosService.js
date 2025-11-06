import api from './api';

export const contratosService = {
  getAll: async () => {
    const response = await api.get('/contratos');
    return response.data;
  },

  create: async (contratoData) => {
    const response = await api.post('/contratos', contratoData);
    return response.data;
  }
};
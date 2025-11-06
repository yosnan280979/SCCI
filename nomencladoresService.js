import api from './api';

export const nomencladoresService = {
  // Países
  getPaises: async () => {
    const response = await api.get('/nomencladores/paises');
    return response.data;
  },

  createPais: async (paisData) => {
    const response = await api.post('/nomencladores/paises', paisData);
    return response.data;
  }
};
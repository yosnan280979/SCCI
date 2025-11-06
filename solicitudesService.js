import api from './api';

export const solicitudesService = {
  getAll: async () => {
    const response = await api.get('/solicitudes');
    return response.data;
  },

  create: async (solicitudData) => {
    const response = await api.post('/solicitudes', solicitudData);
    return response.data;
  }
};
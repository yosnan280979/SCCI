import api from './api';

export const asignacionesService = {
  // GET todas las asignaciones
  getAll: async () => {
    const response = await api.get('/asignaciones');
    return response.data;
  },

  // GET asignación por ID
  getById: async (id) => {
    const response = await api.get(`/asignaciones/${id}`);
    return response.data;
  },

  // POST nueva asignación
  create: async (asignacionData) => {
    const response = await api.post('/asignaciones', asignacionData);
    return response.data;
  },

  // PUT actualizar asignación
  update: async (id, asignacionData) => {
    const response = await api.put(`/asignaciones/${id}`, asignacionData);
    return response.data;
  },

  // DELETE eliminar asignación
  delete: async (id) => {
    const response = await api.delete(`/asignaciones/${id}`);
    return response.data;
  }
};
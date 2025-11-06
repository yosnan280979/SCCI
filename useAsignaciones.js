import { useState, useEffect } from 'react';
import { asignacionesService } from '../services/asignacionesService';

export const useAsignaciones = () => {
  const [asignaciones, setAsignaciones] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  const fetchAsignaciones = async () => {
    setLoading(true);
    setError(null);
    try {
      const response = await asignacionesService.getAll();
      if (response.success) {
        setAsignaciones(response.data);
      } else {
        setError(response.message || 'Error al cargar asignaciones');
      }
    } catch (err) {
      const errorMessage = err.response?.data?.message || err.message || 'Error de conexión';
      setError(errorMessage);
      console.error('Error en fetchAsignaciones:', err);
    } finally {
      setLoading(false);
    }
  };

  const createAsignacion = async (asignacionData) => {
    try {
      const response = await asignacionesService.create(asignacionData);
      if (response.success) {
        await fetchAsignaciones(); // Recargar la lista
        return { success: true, data: response.data };
      } else {
        return { success: false, error: response.message };
      }
    } catch (err) {
      const errorMessage = err.response?.data?.message || err.message || 'Error al crear asignación';
      return { success: false, error: errorMessage };
    }
  };

  const updateAsignacion = async (id, asignacionData) => {
    try {
      const response = await asignacionesService.update(id, asignacionData);
      if (response.success) {
        await fetchAsignaciones(); // Recargar la lista
        return { success: true, data: response.data };
      } else {
        return { success: false, error: response.message };
      }
    } catch (err) {
      const errorMessage = err.response?.data?.message || err.message || 'Error al actualizar asignación';
      return { success: false, error: errorMessage };
    }
  };

  const deleteAsignacion = async (id) => {
    try {
      const response = await asignacionesService.delete(id);
      if (response.success) {
        await fetchAsignaciones(); // Recargar la lista
        return { success: true, message: response.message };
      } else {
        return { success: false, error: response.message };
      }
    } catch (err) {
      const errorMessage = err.response?.data?.message || err.message || 'Error al eliminar asignación';
      return { success: false, error: errorMessage };
    }
  };

  useEffect(() => {
    fetchAsignaciones();
  }, []);

  return {
    asignaciones,
    loading,
    error,
    refetch: fetchAsignaciones,
    createAsignacion,
    updateAsignacion,
    deleteAsignacion
  };
};
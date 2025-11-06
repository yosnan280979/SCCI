import { useState, useEffect } from 'react';
import { solicitudesService } from '../services/solicitudesService';

export const useSolicitudes = () => {
  const [solicitudes, setSolicitudes] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  const fetchSolicitudes = async () => {
    setLoading(true);
    setError(null);
    try {
      const response = await solicitudesService.getAll();
      if (response.success) {
        setSolicitudes(response.data);
      } else {
        setError(response.message || 'Error al cargar solicitudes');
      }
    } catch (err) {
      const errorMessage = err.response?.data?.message || err.message || 'Error de conexión';
      setError(errorMessage);
      console.error('Error en fetchSolicitudes:', err);
    } finally {
      setLoading(false);
    }
  };

  const createSolicitud = async (solicitudData) => {
    try {
      const response = await solicitudesService.create(solicitudData);
      if (response.success) {
        await fetchSolicitudes(); // Recargar la lista
        return { success: true, data: response.data };
      } else {
        return { success: false, error: response.message };
      }
    } catch (err) {
      const errorMessage = err.response?.data?.message || err.message || 'Error al crear solicitud';
      return { success: false, error: errorMessage };
    }
  };

  useEffect(() => {
    fetchSolicitudes();
  }, []);

  return {
    solicitudes,
    loading,
    error,
    refetch: fetchSolicitudes,
    createSolicitud
  };
};
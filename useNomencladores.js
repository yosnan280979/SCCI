import { useState, useEffect } from 'react';
import { nomencladoresService } from '../services/nomencladoresService';

export const useNomencladores = () => {
  const [nomencladores, setNomencladores] = useState({
    paises: [],
  });
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  const fetchPaises = async () => {
    setLoading(true);
    try {
      const response = await nomencladoresService.getPaises();
      if (response.success) {
        setNomencladores(prev => ({
          ...prev,
          paises: response.data
        }));
      } else {
        setError(response.message || 'Error al cargar países');
      }
    } catch (err) {
      const errorMessage = err.response?.data?.message || err.message || 'Error de conexión';
      setError(errorMessage);
      console.error('Error en fetchPaises:', err);
    } finally {
      setLoading(false);
    }
  };

  const createPais = async (paisData) => {
    try {
      const response = await nomencladoresService.createPais(paisData);
      if (response.success) {
        await fetchPaises(); // Recargar la lista
        return { success: true, data: response.data };
      } else {
        return { success: false, error: response.message };
      }
    } catch (err) {
      const errorMessage = err.response?.data?.message || err.message || 'Error al crear país';
      return { success: false, error: errorMessage };
    }
  };

  useEffect(() => {
    fetchPaises();
  }, []);

  return {
    nomencladores,
    loading,
    error,
    refetchPaises: fetchPaises,
    createPais
  };
};
import axios from 'axios';

const API_URL = 'http://localhost:8000/api';

const api = {
    // Listar todos los proyectos
    getProjects: (params = {}) => {
        return axios.get(`${API_URL}/projects`, { params });
    },

    // Detalle de un proyecto
    getProject: (id) => {
        return axios.get(`${API_URL}/projects/${id}`);
    },

    // Proyectos de un emprendedor
    getProjectsByEntrepreneur: (userId) => {
        return axios.get(`${API_URL}/projects/entrepreneur/${userId}`);
    },

    // Crear proyecto
    createProject: (data) => {
        return axios.post(`${API_URL}/projects`, data);
    },

    // Actualizar proyecto
    updateProject: (id, data) => {
        return axios.put(`${API_URL}/projects/${id}`, data);
    },

    // Eliminar proyecto
    deleteProject: (id, userId) => {
        return axios.delete(`${API_URL}/projects/${id}`, {
            data: { user_id: userId }
        });
    },
};

export default api;

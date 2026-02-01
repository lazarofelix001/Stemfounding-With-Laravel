import React, { useState, useEffect } from 'react';
import api from '../api';

function ProjectForm({ userId, editProjectId, onSuccess, onCancel }) {
    const [formData, setFormData] = useState({
        title: '',
        description: '',
        image_url: '',
        video_url: '',
        min_funding: '',
        max_funding: '',
        deadline: '',
    });
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState(null);
    const isEditing = !!editProjectId;

    // Si estamos editando, cargar datos del proyecto
    useEffect(() => {
        if (isEditing) {
            const fetchProject = async () => {
                try {
                    const response = await api.getProject(editProjectId);
                    const project = response.data.data;
                    setFormData({
                        title: project.title,
                        description: project.description,
                        image_url: project.image_url,
                        video_url: project.video_url || '',
                        min_funding: project.min_funding,
                        max_funding: project.max_funding,
                        deadline: project.deadline,
                    });
                } catch (err) {
                    setError('Error al cargar datos del proyecto');
                }
            };
            fetchProject();
        }
    }, [editProjectId]);

    const handleChange = (e) => {
        setFormData({ ...formData, [e.target.name]: e.target.value });
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setError(null);

        try {
            const data = { ...formData, user_id: userId };

            if (isEditing) {
                await api.updateProject(editProjectId, data);
                alert('Proyecto actualizado correctamente');
            } else {
                await api.createProject(data);
                alert('Proyecto creado correctamente');
            }
            onSuccess();
        } catch (err) {
            setError(err.response?.data?.message || 'Error al guardar proyecto');
        } finally {
            setLoading(false);
        }
    };
}

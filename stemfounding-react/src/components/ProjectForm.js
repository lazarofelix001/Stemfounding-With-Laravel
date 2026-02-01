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
    
    return (
        <div style={{ maxWidth: '600px', margin: '20px auto', padding: '0 20px' }}>
            <div style={cardStyle}>
                <h2 style={{ marginTop: 0 }}>{isEditing ? 'Editar Proyecto' : 'Crear Proyecto'}</h2>

                {error && <div style={{ color: 'red', marginBottom: '12px' }}>{error}</div>}

                <form onSubmit={handleSubmit}>
                    <div style={fieldStyle}>
                        <label style={labelStyle}>Título *</label>
                        <input
                            type="text"
                            name="title"
                            value={formData.title}
                            onChange={handleChange}
                            style={inputStyle}
                            required
                        />
                    </div>

                    <div style={fieldStyle}>
                        <label style={labelStyle}>Descripción *</label>
                        <textarea
                            name="description"
                            value={formData.description}
                            onChange={handleChange}
                            rows={4}
                            style={{ ...inputStyle, resize: 'vertical' }}
                            required
                        />
                    </div>

                    <div style={fieldStyle}>
                        <label style={labelStyle}>URL de Imagen *</label>
                        <input
                            type="url"
                            name="image_url"
                            value={formData.image_url}
                            onChange={handleChange}
                            style={inputStyle}
                            placeholder="https://ejemplo.com/imagen.jpg"
                            required
                        />
                    </div>

                    <div style={fieldStyle}>
                        <label style={labelStyle}>URL de Video (Opcional)</label>
                        <input
                            type="url"
                            name="video_url"
                            value={formData.video_url}
                            onChange={handleChange}
                            style={inputStyle}
                            placeholder="https://youtube.com/watch?v=..."
                        />
                    </div>

                    <div style={{ display: 'flex', gap: '16px' }}>
                        <div style={{ ...fieldStyle, flex: 1 }}>
                            <label style={labelStyle}>Financiación Mínima (€) *</label>
                            <input
                                type="number"
                                name="min_funding"
                                value={formData.min_funding}
                                onChange={handleChange}
                                style={inputStyle}
                                min="1"
                                step="0.01"
                                required
                            />
                        </div>

                        <div style={{ ...fieldStyle, flex: 1 }}>
                            <label style={labelStyle}>Financiación Máxima (€) *</label>
                            <input
                                type="number"
                                name="max_funding"
                                value={formData.max_funding}
                                onChange={handleChange}
                                style={inputStyle}
                                min="1"
                                step="0.01"
                                required
                            />
                        </div>
                    </div>

                    <div style={fieldStyle}>
                        <label style={labelStyle}>Fecha Límite *</label>
                        <input
                            type="date"
                            name="deadline"
                            value={formData.deadline}
                            onChange={handleChange}
                            style={inputStyle}
                            required
                        />
                    </div>

                    <div style={{ display: 'flex', gap: '10px', marginTop: '20px' }}>
                        <button type="submit" disabled={loading} style={btnPrimary}>
                            {loading ? 'Guardando...' : isEditing ? 'Guardar Cambios' : 'Crear Proyecto'}
                        </button>
                        <button type="button" onClick={onCancel} style={btnSecondary}>
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    );

}
const cardStyle = {
    border: '1px solid #ddd',
    borderRadius: '8px',
    padding: '24px',
    background: 'white',
};

const fieldStyle = { marginBottom: '16px' };
const labelStyle = { display: 'block', marginBottom: '4px', fontWeight: 'bold', fontSize: '14px' };
const inputStyle = {
    width: '100%',
    padding: '8px 10px',
    border: '1px solid #ccc',
    borderRadius: '4px',
    fontSize: '14px',
    boxSizing: 'border-box',
};

const btnPrimary = {
    padding: '8px 20px',
    background: '#007bff',
    color: 'white',
    border: 'none',
    borderRadius: '4px',
    cursor: 'pointer',
    fontSize: '14px',
};

const btnSecondary = {
    padding: '8px 20px',
    background: '#6c757d',
    color: 'white',
    border: 'none',
    borderRadius: '4px',
    cursor: 'pointer',
    fontSize: '14px',
};

export default ProjectForm;

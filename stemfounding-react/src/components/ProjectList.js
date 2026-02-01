import React, { useState, useEffect } from 'react';
import api from '../api';

function ProjectList({ userId, onSelectProject, onEdit }) {
    const [projects, setProjects] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [filter, setFilter] = useState('all');

    const fetchProjects = async () => {
        try {
            setLoading(true);
            const params = userId ? { status: filter !== 'all' ? filter : undefined } : {};
            const response = userId
                ? await api.getProjectsByEntrepreneur(userId)
                : await api.getProjects(params);

            const data = response.data.data;
            setProjects(data);
            setError(null);
        } catch (err) {
            setError('Error al cargar proyectos');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchProjects();
    }, [userId, filter]);

    const handleDelete = async (project) => {
        if (!window.confirm('¿Estás seguro de eliminar este proyecto?')) return;

        try {
            await api.deleteProject(project.id, userId);
            alert('Proyecto eliminado correctamente');
            fetchProjects();
        } catch (err) {
            alert(err.response?.data?.message || 'Error al eliminar');
        }
    };
  if (loading) return <p>Cargando proyectos...</p>;
    if (error) return <p style={{ color: 'red' }}>{error}</p>;

    return (
        <div style={{ maxWidth: '900px', margin: '20px auto', padding: '0 20px' }}>
            <h2>Mis Proyectos</h2>

            {/* Filtros */}
            <div style={{ display: 'flex', gap: '8px', marginBottom: '20px' }}>
                {['all', 'pending', 'active', 'inactive', 'rejected'].map((status) => (
                    <button
                        key={status}
                        onClick={() => setFilter(status)}
                        style={{
                            padding: '6px 12px',
                            background: filter === status ? '#007bff' : '#eee',
                            color: filter === status ? 'white' : '#333',
                            border: 'none',
                            borderRadius: '4px',
                            cursor: 'pointer',
                        }}
                    >
                        {status.charAt(0).toUpperCase() + status.slice(1)}
                    </button>
                ))}
            </div>

            {projects.length === 0 ? (
                <p>No tienes proyectos.</p>
            ) : (
                <div style={{ display: 'flex', flexDirection: 'column', gap: '16px' }}>
                    {projects
                        .filter((p) => filter === 'all' || p.status === filter)
                        .map((project) => (
                            <div key={project.id} style={cardStyle}>
                                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start' }}>
                                    <div>
                                        <h3 style={{ margin: '0 0 4px' }}>{project.title}</h3>
                                        <span style={badgeStyle(project.status)}>{project.status}</span>
                                    </div>
                                    <div style={{ display: 'flex', gap: '8px' }}>
                                        <button onClick={() => onSelectProject(project.id)} style={actionBtn('#007bff')}>
                                            Ver
                                        </button>
                                        {(project.status === 'pending' || (project.status === 'active')) && (
                                            <button onClick={() => onEdit(project.id)} style={actionBtn('#ffc107')}>
                                                Editar
                                            </button>
                                        )}
                                        {(project.status === 'pending' || project.status === 'rejected') && (
                                            <button onClick={() => handleDelete(project)} style={actionBtn('#dc3545')}>
                                                Eliminar
                                            </button>
                                        )}
                                    </div>
                                </div>

                                <p style={{ margin: '8px 0', color: '#555' }}>{project.description.substring(0, 100)}...</p>

                                {/* Barra de progreso */}
                                <div style={{ background: '#eee', borderRadius: '4px', height: '20px', marginTop: '8px' }}>
                                    <div
                                        style={{
                                            width: `${Math.min(100, (project.current_funding / project.max_funding) * 100)}%`,
                                            background: '#28a745',
                                            height: '100%',
                                            borderRadius: '4px',
                                            display: 'flex',
                                            alignItems: 'center',
                                            justifyContent: 'center',
                                            color: 'white',
                                            fontSize: '12px',
                                        }}
                                    >
                                        {Math.round((project.current_funding / project.max_funding) * 100)}%
                                    </div>
                                </div>

                                <div style={{ display: 'flex', justifyContent: 'space-between', marginTop: '8px', fontSize: '14px', color: '#666' }}>
                                    <span>€{Number(project.current_funding).toFixed(2)} / €{Number(project.max_funding).toFixed(2)}</span>
                                    <span>Límite: {project.deadline}</span>
                                </div>
                            </div>
                        ))}
                </div>
            )}
        </div>
    );
}
const cardStyle = {
    border: '1px solid #ddd',
    borderRadius: '8px',
    padding: '16px',
    background: 'white',
};

const actionBtn = (color) => ({
    padding: '4px 10px',
    background: color,
    color: 'white',
    border: 'none',
    borderRadius: '4px',
    cursor: 'pointer',
    fontSize: '13px',
});

const badgeStyle = (status) => ({
    padding: '2px 8px',
    borderRadius: '12px',
    fontSize: '12px',
    background: status === 'active' ? '#d4edda' : status === 'pending' ? '#fff3cd' : status === 'rejected' ? '#f8d7da' : '#e2e3e5',
    color: status === 'active' ? '#155724' : status === 'pending' ? '#856404' : status === 'rejected' ? '#721c24' : '#383d41',
});

export default ProjectList;

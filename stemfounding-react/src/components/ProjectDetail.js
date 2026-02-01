import React, { useState, useEffect } from 'react';
import api from '../api';

function ProjectDetail({ projectId, onBack }) {
    const [project, setProject] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const fetchProject = async () => {
            try {
                const response = await api.getProject(projectId);
                setProject(response.data.data);
            } catch (err) {
                alert('Error al cargar proyecto');
                onBack();
            } finally {
                setLoading(false);
            }
        };

        fetchProject();
    }, [projectId]);

    if (loading) return <p>Cargando...</p>;
    if (!project) return null;

    const percentage = Math.min(100, (project.current_funding / project.max_funding) * 100);

    return (
        <div style={{ maxWidth: '800px', margin: '20px auto', padding: '0 20px' }}>
            <button onClick={onBack} style={{ marginBottom: '16px', padding: '6px 12px', cursor: 'pointer' }}>
                ← Volver
            </button>

            <div style={cardStyle}>
                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
                    <h2 style={{ margin: 0 }}>{project.title}</h2>
                    <span style={badgeStyle(project.status)}>{project.status}</span>
                </div>

                <p style={{ color: '#555', marginTop: '8px' }}>
                    Creado por: <strong>{project.user?.name}</strong>
                </p>

                <p>{project.description}</p>

                {/* Financiación */}
                <div style={{ background: '#f8f9fa', borderRadius: '8px', padding: '16px', margin: '16px 0' }}>
                    <h4 style={{ margin: '0 0 8px' }}>Financiación</h4>
                    <div style={{ background: '#eee', borderRadius: '4px', height: '25px' }}>
                        <div
                            style={{
                                width: `${percentage}%`,
                                background: '#28a745',
                                height: '100%',
                                borderRadius: '4px',
                                display: 'flex',
                                alignItems: 'center',
                                justifyContent: 'center',
                                color: 'white',
                                fontSize: '13px',
                            }}
                        >
                            {Math.round(percentage)}%
                        </div>
                    </div>
                    <div style={{ display: 'flex', justifyContent: 'space-between', marginTop: '8px', fontSize: '14px' }}>
                        <span><strong>Actual:</strong> €{Number(project.current_funding).toFixed(2)}</span>
                        <span><strong>Mínimo:</strong> €{Number(project.min_funding).toFixed(2)}</span>
                        <span><strong>Máximo:</strong> €{Number(project.max_funding).toFixed(2)}</span>
                    </div>
                    <p style={{ marginTop: '8px', fontSize: '14px', color: '#666' }}>
                        Fecha límite: {project.deadline}
                    </p>
                </div>

  )
}

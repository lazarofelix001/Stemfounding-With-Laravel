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
                {project.investments && project.investments.length > 0 && (
                    <div>
                        <h4>Inversiones Recibidas</h4>
                        <table style={{ width: '100%', borderCollapse: 'collapse' }}>
                            <thead>
                                <tr style={{ background: '#f8f9fa' }}>
                                    <th style={thStyle}>Fecha</th>
                                    <th style={thStyle}>Inversor</th>
                                    <th style={thStyle}>Importe</th>
                                    <th style={thStyle}>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                {project.investments.map((inv) => (
                                    <tr key={inv.id} style={{ borderBottom: '1px solid #eee' }}>
                                        <td style={tdStyle}>{inv.created_at}</td>
                                        <td style={tdStyle}>{inv.user?.name}</td>
                                        <td style={tdStyle}>€{Number(inv.amount).toFixed(2)}</td>
                                        <td style={tdStyle}>{inv.status}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}

                {/* Historial */}
                {project.updates && project.updates.length > 0 && (
                    <div style={{ marginTop: '24px' }}>
                        <h4>Historial de Cambios</h4>
                        {project.updates.map((update) => (
                            <div key={update.id} style={{ border: '1px solid #eee', borderRadius: '6px', padding: '10px', marginBottom: '8px' }}>
                                <div style={{ display: 'flex', justifyContent: 'space-between' }}>
                                    <strong>{update.description}</strong>
                                    <small style={{ color: '#999' }}>{update.created_at}</small>
                                </div>
                            </div>
                        ))}
                    </div>
                )}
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

const badgeStyle = (status) => ({
    padding: '4px 10px',
    borderRadius: '12px',
    fontSize: '13px',
    background: status === 'active' ? '#d4edda' : status === 'pending' ? '#fff3cd' : status === 'rejected' ? '#f8d7da' : '#e2e3e5',
    color: status === 'active' ? '#155724' : status === 'pending' ? '#856404' : status === 'rejected' ? '#721c24' : '#383d41',
});

const thStyle = { padding: '8px', textAlign: 'left', borderBottom: '2px solid #eee' };
const tdStyle = { padding: '8px', borderBottom: '1px solid #eee' };

export default ProjectDetail;

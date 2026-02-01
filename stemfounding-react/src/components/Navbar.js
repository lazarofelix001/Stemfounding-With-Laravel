import React from 'react';

function Navbar({ currentView, setCurrentView, userId, setUserId }) {
    return (
        <nav style={{ background: '#333', padding: '10px 20px', display: 'flex', alignItems: 'center', gap: '20px' }}>
            <strong style={{ color: 'white', fontSize: '18px', cursor: 'pointer' }} onClick={() => setCurrentView('list')}>
                STEMFounding
            </strong>

            <button onClick={() => setCurrentView('list')} style={btnStyle}>
                Mis Proyectos
            </button>

            <button onClick={() => setCurrentView('create')} style={btnStyle}>
                Crear Proyecto
            </button>

            <div style={{ marginLeft: 'auto', display: 'flex', alignItems: 'center', gap: '10px' }}>
                <label style={{ color: 'white' }}>
                    User ID:
                    <input
                        type="number"
                        value={userId}
                        onChange={(e) => setUserId(e.target.value)}
                        style={{ marginLeft: '5px', padding: '4px', width: '60px' }}
                    />
                </label>
            </div>
        </nav>
    );
}

const btnStyle = {
    padding: '6px 12px',
    background: '#555',
    color: 'white',
    border: 'none',
    borderRadius: '4px',
    cursor: 'pointer',
};

export default Navbar;

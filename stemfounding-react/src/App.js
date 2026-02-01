import React, { useState } from 'react';
import Navbar from './components/Navbar';
import ProjectList from './components/ProjectList';
import ProjectDetail from './components/ProjectDetail';
import ProjectForm from './components/ProjectForm';

function App() {
    const [currentView, setCurrentView] = useState('list');
    const [selectedProjectId, setSelectedProjectId] = useState(null);
    const [editProjectId, setEditProjectId] = useState(null);
    const [userId, setUserId] = useState('');

    const handleSelectProject = (id) => {
        setSelectedProjectId(id);
        setCurrentView('detail');
    };

    const handleEdit = (id) => {
        setEditProjectId(id);
        setCurrentView('edit');
    };

    const handleSuccess = () => {
        setCurrentView('list');
        setEditProjectId(null);
    };

    const renderView = () => {
        switch (currentView) {
            case 'list':
                return (
                    <ProjectList
                        userId={userId}
                        onSelectProject={handleSelectProject}
                        onEdit={handleEdit}
                    />
                );
            case 'detail':
                return (
                    <ProjectDetail
                        projectId={selectedProjectId}
                        onBack={() => setCurrentView('list')}
                    />
                );
            case 'create':
                return (
                    <ProjectForm
                        userId={userId}
                        onSuccess={handleSuccess}
                        onCancel={() => setCurrentView('list')}
                    />
                );
            case 'edit':
                return (
                    <ProjectForm
                        userId={userId}
                        editProjectId={editProjectId}
                        onSuccess={handleSuccess}
                        onCancel={() => setCurrentView('list')}
                    />
                );
            default:
                return null;
        }
    };

    return (
        <div>
            <Navbar
                currentView={currentView}
                setCurrentView={setCurrentView}
                userId={userId}
                setUserId={setUserId}
            />
            {renderView()}
        </div>
    );
}

export default App;

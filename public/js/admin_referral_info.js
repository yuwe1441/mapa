document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const addRecipientBtn = document.getElementById('addRecipientBtn');
    const recipientModal = document.getElementById('recipientModal');
    const closeModal = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('cancelBtn');
    const recipientForm = document.getElementById('recipientForm');
    const modalTitle = document.getElementById('modalTitle');
    const saveBtn = document.getElementById('saveBtn');
    const searchInput = document.getElementById('searchInput');
    
    let currentRecipientId = null;
    let isEditMode = false;

    // CSRF Token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Show notification
    function showNotification(message, type = 'success') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            <span>${message}</span>
            <button class="notification-close">&times;</button>
        `;

        // Add to page
        document.body.appendChild(notification);

        // Show notification
        setTimeout(() => notification.classList.add('show'), 100);

        // Auto remove after 5 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 5000);

        // Manual close
        notification.querySelector('.notification-close').addEventListener('click', () => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        });
    }

    // Open modal
    function openModal(editMode = false, recipientData = null) {
        isEditMode = editMode;
        currentRecipientId = recipientData ? recipientData.id : null;
        
        modalTitle.textContent = editMode ? 'Edit Recipient' : 'Add New Recipient';
        saveBtn.textContent = editMode ? 'Update Recipient' : 'Save Recipient';
        
        if (editMode && recipientData) {
            document.getElementById('recipientName').value = recipientData.name || '';
            document.getElementById('recipientEmail').value = recipientData.email || '';
            document.getElementById('recipientRole').value = recipientData.role || '';
        } else {
            recipientForm.reset();
        }
        
        recipientModal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    // Close modal
    function closeModalFunc() {
        recipientModal.classList.remove('show');
        document.body.style.overflow = '';
        recipientForm.reset();
        currentRecipientId = null;
        isEditMode = false;
    }

    // Event Listeners
    addRecipientBtn.addEventListener('click', () => openModal(false));
    closeModal.addEventListener('click', closeModalFunc);
    cancelBtn.addEventListener('click', closeModalFunc);

    // Close modal on outside click
    recipientModal.addEventListener('click', (e) => {
        if (e.target === recipientModal) {
            closeModalFunc();
        }
    });

    // Form submission
    recipientForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(recipientForm);
        const data = Object.fromEntries(formData.entries());
        
        const url = isEditMode 
            ? `/admin/referral-info/${currentRecipientId}`
            : '/admin/referral-info';
        
        const method = isEditMode ? 'PUT' : 'POST';
        
        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            
            if (result.success) {
                showNotification(result.message, 'success');
                closeModalFunc();
                // Reload page to show updated data
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                if (result.errors) {
                    let errorMessage = '';
                    Object.values(result.errors).forEach(error => {
                        errorMessage += error.join(', ') + ' ';
                    });
                    showNotification(errorMessage.trim(), 'error');
                } else {
                    showNotification('An error occurred. Please try again.', 'error');
                }
            }
        } catch (error) {
            console.error('Error:', error);
            showNotification('An error occurred. Please try again.', 'error');
        }
    });

    // Edit button click
    document.addEventListener('click', (e) => {
        if (e.target.closest('.edit-btn')) {
            const btn = e.target.closest('.edit-btn');
            const recipientId = btn.getAttribute('data-id');
            const row = btn.closest('tr');
            
            const recipientData = {
                id: recipientId,
                name: row.cells[0].textContent.trim(),
                email: row.cells[1].textContent.trim(),
                role: row.cells[2].textContent.trim() === 'N/A' ? '' : row.cells[2].textContent.trim()
            };
            
            openModal(true, recipientData);
        }
    });

    // Delete button click
    document.addEventListener('click', async (e) => {
        if (e.target.closest('.delete-btn')) {
            const btn = e.target.closest('.delete-btn');
            const recipientId = btn.getAttribute('data-id');
            const row = btn.closest('tr');
            const recipientName = row.cells[0].textContent.trim();
            
            if (confirm(`Are you sure you want to delete "${recipientName}"? This action cannot be undone.`)) {
                try {
                    const response = await fetch(`/admin/referral-info/${recipientId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                        }
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        showNotification(result.message, 'success');
                        // Remove row from table
                        row.remove();
                        
                        // Check if table is empty
                        const tbody = document.querySelector('#recipientsTable tbody');
                        if (tbody.children.length === 0) {
                            tbody.innerHTML = `
                                <tr>
                                    <td colspan="6" class="no-data">
                                        <i class="fas fa-inbox"></i>
                                        <p>No recipients found</p>
                                    </td>
                                </tr>
                            `;
                        }
                    } else {
                        showNotification('Failed to delete recipient. Please try again.', 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showNotification('An error occurred. Please try again.', 'error');
                }
            }
        }
    });

    // Toggle status button click
    document.addEventListener('click', async (e) => {
        if (e.target.closest('.toggle-btn')) {
            const btn = e.target.closest('.toggle-btn');
            const recipientId = btn.getAttribute('data-id');
            const row = btn.closest('tr');
            
            try {
                const response = await fetch(`/admin/referral-info/${recipientId}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                    }
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showNotification(result.message, 'success');
                    
                    // Update status badge
                    const statusBadge = row.querySelector('.status-badge');
                    const icon = btn.querySelector('i');
                    
                    if (result.recipient.active) {
                        statusBadge.className = 'status-badge active';
                        statusBadge.textContent = 'Active';
                        icon.className = 'fas fa-eye-slash';
                        btn.title = 'Deactivate';
                    } else {
                        statusBadge.className = 'status-badge inactive';
                        statusBadge.textContent = 'Inactive';
                        icon.className = 'fas fa-eye';
                        btn.title = 'Activate';
                    }
                } else {
                    showNotification('Failed to update status. Please try again.', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('An error occurred. Please try again.', 'error');
            }
        }
    });

    // Search functionality
    searchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#recipientsTable tbody tr');
        
        rows.forEach(row => {
            if (row.querySelector('.no-data')) return;
            
            const name = row.cells[0].textContent.toLowerCase();
            const email = row.cells[1].textContent.toLowerCase();
            const role = row.cells[2].textContent.toLowerCase();
            
            const matches = name.includes(searchTerm) || 
                          email.includes(searchTerm) || 
                          role.includes(searchTerm);
            
            row.style.display = matches ? '' : 'none';
        });
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', (e) => {
        // Escape key to close modal
        if (e.key === 'Escape' && recipientModal.classList.contains('show')) {
            closeModalFunc();
        }
        
        // Ctrl+N to add new recipient
        if (e.ctrlKey && e.key === 'n') {
            e.preventDefault();
            openModal(false);
        }
    });
});

// Add notification styles if not already present
if (!document.querySelector('style[data-notification-styles]')) {
    const style = document.createElement('style');
    style.setAttribute('data-notification-styles', 'true');
    style.textContent = `
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #4CAF50;
            color: white;
            padding: 15px 20px;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 10001;
            transform: translateX(120%);
            opacity: 0;
            transition: all 0.3s ease;
            max-width: 400px;
        }
        
        .notification.show {
            transform: translateX(0);
            opacity: 1;
        }
        
        .notification.error {
            background: #f44336;
        }
        
        .notification-close {
            background: none;
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
            margin-left: auto;
            opacity: 0.8;
        }
        
        .notification-close:hover {
            opacity: 1;
        }
    `;
    document.head.appendChild(style);
}

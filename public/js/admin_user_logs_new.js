document.addEventListener('DOMContentLoaded', function() {
    // Get all necessary DOM elements
    const actionFilterBtn = document.getElementById('actionFilterBtn');
    const actionFilterDropdown = document.getElementById('actionFilterDropdown');
    const searchInput = document.getElementById('log-search');
    const searchButton = document.getElementById('search-button');
    const clearButton = document.querySelector('.clear-search');
    const actionCheckboxes = document.querySelectorAll('input[name="action"]');
    const tableRows = document.querySelectorAll('.logs-table tbody tr:not(.no-results-row)');
    
    // Initialize the table to show all rows
    function initializeTable() {
        tableRows.forEach(row => {
            row.style.display = '';
        });
        
        // Remove any existing no-results rows
        document.querySelectorAll('.no-results-row').forEach(row => row.remove());
    }
    
    // Filter logs based on search and filters
    function filterLogs() {
        const searchTerm = searchInput.value.trim().toLowerCase();
        const selectedActions = Array.from(actionCheckboxes)
            .filter(checkbox => checkbox.checked)
            .map(checkbox => checkbox.value.toLowerCase());
        
        let hasVisibleRows = false;
        
        // Remove any existing no-results rows
        document.querySelectorAll('.no-results-row').forEach(row => row.remove());
        
        tableRows.forEach(row => {
            // Get user name from the user cell (4th cell - index 3)
            const userCell = row.cells[3];
            const userName = userCell?.textContent.trim().toLowerCase() || '';
            
            // Get date from the date cell (1st cell - index 0)
            const dateCell = row.cells[0];
            const dateText = dateCell?.textContent.trim().toLowerCase() || '';
            
            // Get action from the action cell (3rd cell - index 2)
            const actionCell = row.cells[2];
            const action = actionCell?.textContent.trim().toLowerCase() || '';
            
            // Check if the row matches the search term (either in username or date)
            const matchesSearch = searchTerm === '' || 
                userName.includes(searchTerm) || 
                dateText.includes(searchTerm);
                
            // Check if the row matches the selected action filters
            const matchesAction = selectedActions.length === 0 || 
                selectedActions.some(selectedAction => action.includes(selectedAction));
                
            // Show/hide row based on search and filter
            const shouldShow = matchesSearch && matchesAction;
            row.style.display = shouldShow ? '' : 'none';
            
            if (shouldShow) {
                hasVisibleRows = true;
            }
        });
        
        // Show no results message if no rows are visible
        if (!hasVisibleRows) {
            const tbody = document.querySelector('.logs-table tbody');
            if (tbody) {
                const newRow = document.createElement('tr');
                newRow.className = 'no-results-row';
                newRow.innerHTML = `
                    <td colspan="5" class="text-center">
                        <i class="fas fa-search" style="font-size: 24px; margin-bottom: 10px; display: block; color: #6a1b9a; opacity: 0.7;"></i>
                        <p>No matching logs found. Try adjusting your search or filters.</p>
                    </td>
                `;
                tbody.appendChild(newRow);
            }
        }
    }
    
    // Event Listeners
    if (searchButton) {
        searchButton.addEventListener('click', function() {
            filterLogs();
        });
    }
    
    // Also filter when pressing Enter in the search input
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                filterLogs();
            }
        });
        
        // Show/hide clear button based on input
        searchInput.addEventListener('input', function() {
            if (clearButton) {
                clearButton.style.display = this.value ? 'block' : 'none';
            }
        });
    }
    
    // Clear search
    if (clearButton) {
        clearButton.addEventListener('click', function() {
            if (searchInput) {
                searchInput.value = '';
                this.style.display = 'none';
                initializeTable();
                searchInput.focus();
            }
        });
    }
    
    // Handle action filter changes
    actionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', filterLogs);
    });
    
    // Toggle filter dropdown
    if (actionFilterBtn && actionFilterDropdown) {
        actionFilterBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            actionFilterDropdown.classList.toggle('show');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            actionFilterDropdown.classList.remove('show');
        });
        
        // Prevent dropdown from closing when clicking inside it
        actionFilterDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }
    
    // Initialize the table
    initializeTable();
    
    // Print logs functionality
    const exportButton = document.getElementById('exportButton');
    if (exportButton) {
        exportButton.addEventListener('click', function() {
            // Create and show print confirmation modal
            const modal = document.createElement('div');
            modal.style.position = 'fixed';
            modal.style.top = '0';
            modal.style.left = '0';
            modal.style.width = '100%';
            modal.style.height = '100%';
            modal.style.backgroundColor = 'rgba(0,0,0,0.5)';
            modal.style.display = 'flex';
            modal.style.justifyContent = 'center';
            modal.style.alignItems = 'center';
            modal.style.zIndex = '1000';
            
            modal.innerHTML = `
                <div style="background: white; padding: 25px; border-radius: 8px; width: 350px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                    <h3 style="color: #6a1b9a; margin-top: 0;">Print Preview</h3>
                    <p>Your print preview will open in a new window.</p>
                    <div style="margin-top: 20px; display: flex; justify-content: center; gap: 10px;">
                        <button id="confirmPrint" style="padding: 8px 20px; background-color: #6a1b9a; color: white; border: none; border-radius: 4px; cursor: pointer;">
                            Continue
                        </button>
                        <button id="cancelPrint" style="padding: 8px 20px; background-color: #f0f0f0; border: 1px solid #ddd; border-radius: 4px; cursor: pointer;">
                            Cancel
                        </button>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            
            // Handle confirm button
            modal.querySelector('#confirmPrint').addEventListener('click', function() {
                document.body.removeChild(modal);
                // Create a print-friendly version of the table
                const printWindow = window.open('', '_blank');
            
            // Get the current date and time for the print header
            const now = new Date();
            const formattedDate = now.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            
            // Get visible rows (filtered by search/filters)
            const visibleRows = Array.from(document.querySelectorAll('.logs-table tbody tr:not(.no-results-row)')).filter(row => {
                return row.style.display !== 'none';
            });
            
            // Skip if no rows to print
            if (visibleRows.length === 0) {
                alert('No data to print');
                return;
            }
            
            // Create print content
            let printContent = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>User Activity Logs - ${formattedDate}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        h1 { color: #6a1b9a; margin-bottom: 10px; }
                        .print-header { margin-bottom: 20px; }
                        .print-date { color: #666; margin-bottom: 20px; }
                        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                        th { background-color: #6a1b9a; color: white; text-align: left; padding: 10px; }
                        td { padding: 8px; border-bottom: 1px solid #ddd; }
                        tr:nth-child(even) { background-color: #f9f9f9; }
                        @media print {
                            @page { size: landscape; margin: 0.5cm; }
                            .no-print { display: none; }
                            button { display: none; }
                        }
                    </style>
                </head>
                <body>
                    <div class="print-header">
                        <h1>User Activity Logs</h1>
                        <div class="print-date">Generated on: ${formattedDate}</div>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Action</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            // Add table rows
            visibleRows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 4) { // Make sure we have enough cells
                    printContent += `
                        <tr>
                            <td>${cells[0].textContent.trim()}</td>
                            <td>${cells[1].textContent.trim()}</td>
                            <td>${cells[2].textContent.trim()}</td>
                            <td>${cells[3].textContent.trim()}</td>
                        </tr>
                    `;
                }
            });
            
            // Close the table and document
            printContent += `
                        </tbody>
                    </table>
                    <div class="no-print" style="margin-top: 20px; text-align: center;">
                        <button onclick="window.print()" style="padding: 8px 16px; background-color: #6a1b9a; color: white; border: none; border-radius: 4px; cursor: pointer;">
                            Print
                        </button>
                        <button onclick="window.close()" style="padding: 8px 16px; margin-left: 10px; background-color: #666; color: white; border: none; border-radius: 4px; cursor: pointer;">
                            Close
                        </button>
                    </div>
                </body>
                </html>
            `;
            
                // Write the content and open print dialog
                printWindow.document.open();
                printWindow.document.write(printContent);
                printWindow.document.close();
                
                // Auto-print when the window loads
                printWindow.onload = function() {
                    setTimeout(function() {
                        printWindow.print();
                    }, 250);
                };
            });
            
            // Handle cancel button
            modal.querySelector('#cancelPrint').addEventListener('click', function() {
                document.body.removeChild(modal);
            });
            
            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    document.body.removeChild(modal);
                }
            });
        });
    }
});
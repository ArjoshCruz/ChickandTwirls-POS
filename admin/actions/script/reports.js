function reloadPage() {
window.location.reload();
}

$(document).ready(function () {
    loadReports();

    $('#filterBtn').click(function () {
        const startDate = $('#startDate').val();
        const endDate = $('#endDate').val();
        loadReports(startDate, endDate);
    });

    async function loadReports(startDate = '', endDate = '') {
        try {
            const response = await fetch('../api/reportsHandler.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'getAllReports',
                    startDate,
                    endDate
                })
            });

            const result = await response.json();
            const tbody = $('#reportsTableBody');
            tbody.empty();

            if (result.status === 'success' && result.data.length > 0) {
                result.data.forEach(report => {
                    const total = parseFloat(report.total || 0);
                    const payment = parseFloat(report.payment_amount || 0);
                    const change = parseFloat(report.change_amount || 0);

                    const dateAdded = new Date(report.date_added);
                    const formattedDate = `${dateAdded.getMonth() + 1}/${dateAdded.getDate()}/${dateAdded.getFullYear()}`;

                    tbody.append(`
                        <tr>
                            <td>${report.id}</td>
                            <td>${report.order_items || 'No items'}</td>
                            <td>₱${total.toFixed(2)}</td>
                            <td>₱${payment.toFixed(2)}</td>
                            <td>₱${change.toFixed(2)}</td>
                            <td>${formattedDate}</td>
                            <td>₱${total.toFixed(2)}</td>
                        </tr>
                    `);
                });

                const totalSum = result.total || '0.00';

                tbody.append(`
                    <tr class="table-secondary fw-bold">
                        <td colspan="6" class="text-end">Total Sum:</td>
                        <td>₱${totalSum}</td>
                    </tr>
                `);
            } else {
                tbody.append('<tr><td colspan="7" class="text-center">No reports found</td></tr>');
            }
        } catch (error) {
            console.error('Error loading reports: ', error);
            Swal.fire('Error', 'Failed to load reports', 'error');
        }
    }

    $('#printBtn').click(function () {
        const printContent = document.querySelector('main').cloneNode(true);
        const printWindow = window.open('', '', 'width=900,height=600');

        printWindow.document.write(`
            <html>
                <head>
                    <title>Print Report</title>
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
                    <style>
                        body { padding: 20px; }
                        button, input { display: none !important; } /* Hide filters & buttons */
                    </style>
                </head>
                <body>
                    ${printContent.outerHTML}
                </body>
            </html>
        `);

        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    });
});

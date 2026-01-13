document.addEventListener('DOMContentLoaded', function() {
    const printBtn = document.getElementById('btn-print-report');

    if (printBtn) {
        printBtn.addEventListener('click', function() {
            // Temporarily add a class to the body to apply print styles
            document.body.classList.add('print-mode');
            
            window.print();
            
            // Remove the class after printing is initiated
            // Use a timeout to ensure styles are removed after the print dialog is handled
            setTimeout(() => {
                document.body.classList.remove('print-mode');
            }, 500);
        });
    }
});
// chart_creation.js

// Fetch sales_amount and expenses_amount data from PHP (replace the URL with your actual PHP endpoint)
fetch('includes/fetch_totals.php')
    .then(response => response.json())
    .then(data => {
        // Extract salesAmount and expensesAmount from the fetched data
        var totalSales = data.totalSales;
        var totalExpenses = data.totalExpenses;

        // Calculate profit (you can customize this based on your business logic)
        var totalIncome = totalSales - totalExpenses;

        // Get the canvas element
        var ctx = document.getElementById('salesExpensesChart').getContext('2d');

        // Create a doughnut chart (change 'pie' to 'doughnut')
        var myDoughnutChart = new Chart(ctx, {
            type: 'doughnut', // Change to 'doughnut'
            data: {
                labels: ['Sales Amount', 'Expenses Amount', 'Profit'],
                datasets: [{
                    data: [totalSales, totalExpenses, totalIncome],
                    backgroundColor: ['#36A2EB', '#FF6384', '#FFCE56'],
                }],
            },
        });
    })
    .catch(error => console.error('Error fetching data for doughnut chart:', error));

document.querySelector('form').addEventListener('submit', function(event) {
    var entryPrice = document.getElementById('entry_price').value;
    var exitPrice = document.getElementById('exit_price').value;

    if (entryPrice <= 0 || exitPrice <= 0) {
        alert('Harga harus lebih besar dari 0');
        event.preventDefault(); // Mencegah form submit
    }
});

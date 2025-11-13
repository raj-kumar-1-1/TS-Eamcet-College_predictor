document.getElementById('compareButton').addEventListener('click', function() {
    
    let checkboxes = document.querySelectorAll('.compare-checkbox:checked');
    
    let selectedColleges = [];
    
    checkboxes.forEach(function(checkbox) {
        selectedColleges.push(checkbox.getAttribute('data-college'));
    });
    
    window.location.href = 'compare.php?colleges=' + encodeURIComponent(selectedColleges.join(','));
});

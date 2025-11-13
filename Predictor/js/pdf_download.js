
async function generatePDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.setFontSize(20);
    doc.text("College Predictor Results", 10, 10);

    doc.setFontSize(12);
    const userDetails = document.querySelector('.user-input-details').innerText.split('\n');
    doc.text("User Input Details:", 10, 30);
    userDetails.forEach((line, index) => {
        doc.text(line.trim(), 10, 40 + index * 10);
    });

    doc.setFontSize(16);
    doc.text("Search Results:", 10, 80);

    const results = document.querySelectorAll('.college-result');
    let yPosition = 90;
    results.forEach((result, index) => {
        if (index > 0 && index % 3 === 0) { 
            doc.addPage();
            yPosition = 20;
        }
        const resultText = result.innerText.split('\n');
        resultText.forEach((line, i) => {
            doc.setFontSize(12);
            doc.text(line.trim(), 10, yPosition + i * 10);
        });
        yPosition += 40; 
    });
    doc.save('college_predictor_results.pdf');
}

document.getElementById('downloadButton').addEventListener('click', generatePDF);

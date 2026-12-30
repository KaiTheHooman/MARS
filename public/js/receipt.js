/**
 * Shared Official Receipt Generator (jsPDF)
 * Tema Majra Archery Shop (Hitam / Kuning Emas)
 * Digunakan oleh: Booking Wizard, Admin Dashboard, & Member Dashboard
 */
window.generateMajraReceipt = function (data) {
    if (!window.jspdf || !window.jspdf.jsPDF) {
        alert('PDF library failed to load. Please refresh the page and try again.');
        return;
    }

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    // Header Hitam / Tema Majra Archery
    doc.setFillColor(18, 19, 17);
    doc.rect(0, 0, 210, 42, 'F');

    doc.setTextColor(250, 204, 21); // Kuning emas
    doc.setFontSize(22);
    doc.setFont(undefined, 'bold');
    doc.text('MAJRA ARCHERY SHOP', 20, 22);

    doc.setTextColor(255, 255, 255);
    doc.setFontSize(10);
    doc.setFont(undefined, 'normal');
    doc.text('OFFICIAL BOOKING RECEIPT', 20, 31);
    doc.text('Ref: ' + (data.ref || '-'), 190, 22, { align: 'right' });
    doc.text('Status: ' + String(data.status || 'Confirmed').toUpperCase(), 190, 31, { align: 'right' });

    // Maklumat Pelanggan & Tempahan
    doc.setTextColor(18, 19, 17);
    let y = 58;

    doc.setFontSize(11);
    doc.setFont(undefined, 'bold');
    doc.text('CUSTOMER & EVENT DETAILS', 20, y);
    y += 4;
    doc.setDrawColor(234, 229, 218);
    doc.line(20, y, 190, y);
    y += 10;

    doc.setFontSize(10);
    const details = [
        ['Customer Name', data.name || '-'],
        ['Event Purpose', (data.purpose || data.event || '-') + (data.pax ? ' (' + data.pax + ' pax)' : '')],
        ['Booking Date', data.dates || '-'],
        ['Time Slot', data.time || '-'],
    ];

    if (data.nric) details.push(['NRIC', data.nric]);
    if (data.phone) details.push(['Contact No.', data.phone]);
    if (data.payment_method && data.payment_method !== '-') {
        details.push(['Payment Method', data.payment_method]);
    }

    details.forEach(([label, value]) => {
        doc.setFont(undefined, 'bold');
        doc.text(label + ':', 20, y);
        doc.setFont(undefined, 'normal');
        doc.text(String(value), 65, y);
        y += 8;
    });

    // Peralatan / Venue
    y += 8;
    doc.setFontSize(11);
    doc.setFont(undefined, 'bold');
    doc.text('RENTAL BREAKDOWN', 20, y);
    y += 4;
    doc.line(20, y, 190, y);
    y += 10;

    doc.setFontSize(10);
    doc.setFont(undefined, 'normal');
    doc.text('- Venue Rental (Majra Archery Range)', 20, y);
    y += 8;

    if (Array.isArray(data.equipment) && data.equipment.length > 0) {
        data.equipment.forEach(item => {
            doc.text('- ' + item, 20, y);
            y += 8;
        });
    } else if (typeof data.equipment === 'string' && data.equipment !== 'Venue only' && data.equipment.trim() !== '') {
        data.equipment.split(',').forEach(item => {
            doc.text('- ' + item.trim(), 20, y);
            y += 8;
        });
    } else {
        doc.setTextColor(107, 114, 128);
        doc.text('  (No additional bow equipment rented)', 20, y);
        doc.setTextColor(18, 19, 17);
        y += 8;
    }

    // Diskaun (jika ada)
    if (data.discount && Number(data.discount) > 0) {
        y += 2;
        doc.setTextColor(22, 101, 52);
        doc.text('- Member Discount: -RM ' + Number(data.discount).toFixed(2), 20, y);
        doc.setTextColor(18, 19, 17);
        y += 8;
    }

    // Kotak Jumlah Bayaran
    y += 10;
    doc.setFillColor(250, 248, 243);
    doc.setDrawColor(234, 229, 218);
    doc.rect(20, y, 170, 20, 'FD');

    doc.setFontSize(12);
    doc.setFont(undefined, 'bold');
    doc.text('TOTAL AMOUNT', 28, y + 13);
    doc.setFontSize(14);
    doc.text('RM ' + Number(data.total || 0).toFixed(2), 182, y + 13, { align: 'right' });

    // Footer
    doc.setFontSize(9);
    doc.setFont(undefined, 'normal');
    doc.setTextColor(107, 114, 128);
    doc.text('Thank you for booking with Majra Archery Shop!', 105, 272, { align: 'center' });
    doc.text('Operating Hours: 8:00 AM - 9:00 PM Daily  |  Generated automatically', 105, 278, { align: 'center' });

    doc.save('Receipt-' + (data.ref || 'Majra') + '.pdf');
};
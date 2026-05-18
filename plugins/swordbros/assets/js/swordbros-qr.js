$(document).ready(function() {
    if ($('.qrcode-box').length) {
        $('.qrcode-box').each(function () {
            var qrcodeUrl = $(this).attr('href');
            var qrcodeElement = $(this).attr('id');
            var width = $(this).data('width') || 64;
            var height = $(this).data('height') || 64;

            // Generate the QR code
            var qrcode = new QRCode(qrcodeElement, {
                text: qrcodeUrl,
                width: width,
                height: height,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });
        });
    }
    $('.qrpage-link').on('click', function () {
        window.open($(this).attr('href'), '_blank');
        return false;
    });
    $('.qrcode-box img').on('click', function () {
        const base64Image = $(this).attr('src');
        openBase64ImageInNewTab(base64Image);
    });
    $('.qrcode-download-image').on('click', function () {
        const image = $($(this).data('target')).find('img');
        const base64Image = image.attr('src');
        const qrcode_url = image.parent('.qrcode-box').data('qrcode_url');
        downloadBase64Image(base64Image, 'qrcode-' + qrcode_url + '.png');
    });
    $('.qrcode-download-pdf').on('click', function () {

        const image = $($(this).data('target')).find('img');
        const base64Image = image.attr('src');
        const qrcode_url = image.parent('.qrcode-box').data('qrcode_url');
        downloadBase64AsPDF(base64Image, 'qrcode-' + qrcode_url + '.pdf');
    });
});
function openBase64ImageInNewTab(base64Image) {
    const image = new Image();
    image.src = base64Image;
    const newTab = window.open();
    newTab.document.body.style.margin = '0';
    newTab.document.body.style.textAlign = 'center';
    newTab.document.body.appendChild(image);
}
function downloadBase64Image(base64, filename = 'image.png') {
    const link = document.createElement('a');
    link.href = base64;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
function downloadBase64AsPDF(base64Image, filename = 'image.pdf') {

    var pdf = new jsPDF('p', 'mm', 'a4');
    pdf.addImage(base64Image, 'PNG', 10, 10, 180, 160); // konum ve boyut ayarlanabilir
    pdf.save(filename);
}

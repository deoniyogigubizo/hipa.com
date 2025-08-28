
var animation = document.getElementById('animation');
var images = [
    'image/1.png',
    'image/2.jpg',
    'image/3 (1).png',
    'image/4.png',
    'image/6.png'
];
// Make sure all these files exist in c:\xampp\htdocs\buyit\website\images\
// If you still get net::ERR_FILE_NOT_FOUND, check that the filenames and extensions match exactly,
// and that the images folder is in the correct location relative to your HTML file.
var currentIndex = 0;

function changeImage() {
    if (currentIndex >= images.length) {
        currentIndex = 0;
    }
    animation.src = images[currentIndex];
    currentIndex++;
}   
setInterval(changeImage, 3000); // Change image every 3 seconds
// Initial image load
if (images.length > 0) {
    animation.src = images[0];
} 
// // script to make fillter section position fixed on scrollpoint 878\
// window.addEventListener('scroll', function() {
//     var fillterSection = document.querySelector('.fillter');
//     if (window.scrollY > 878) {
      
//         fillterSection.style.position = 'fixed';
//         fillterSection.style.top = '0';
//         fillterSection.style.left = '-40px';
//     } else {
//         fillterSection.style.position = 'absolute';
//         fillterSection.style.left = '-10px'
//     }
//      // ensure that if also scroll point reaches 1539 position become aabsolute
//     if (window.scrollY > 1539) {
//         fillterSection.style.position = 'absolute'; 
// }});
// window.addEventListener('scroll', function() {
//     var bottom  = this.document.querySelector('.bottom-nav');
//     if (window.scrollY > 0) {
//         bottom.style.position = 'fixed';
//     }
// })


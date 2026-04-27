const video_btn = document.querySelector('.video-btn');
const image_btn = document.querySelector('.image-btn');
let video = document.querySelector('.video');
let image = document.querySelector('.image');
const t = document.querySelector(".edite");
// image_btn.click();
// console.log(video_btn);
// console.log(image_btn);
video_btn.addEventListener('click', function(){
    if(video.classList == "video dis"){
        image.classList = "image dis";
        video.classList = "video";   
    }
});
image_btn.addEventListener('click', function(){
    // console.log("fff");
    if(image.classList == "image dis"){
        video.classList = "video dis";
        image.classList = "image";
    }
});
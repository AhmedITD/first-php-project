//img\

const the_real_btn_image =  document.querySelector(".file-image");
const the_fake_btn_iamge = document.querySelector(".btn-image");
const the_span_image = document.querySelector(".text-image");
const curImageName = document.querySelector(".curImageName");

let the_error_of_image     //

the_fake_btn_iamge.addEventListener('click', function(ev){
    the_real_btn_image.click();
    ev.preventDefault();
});

the_real_btn_image.addEventListener('change',function(){
    let span_text;
    const the_defult_value_image = "No File Chocin";
    let t = the_real_btn_image.files[0];
    let n = 1;
    if(1 === n){//if(t.type == "image/png" || t.type=="image/jpeg"){
        the_span_image.classList.remove("error");
        for (let i = 0; i < the_real_btn_image.files.length; i++) {
            span_text = the_real_btn_image.files[i].name;
            the_span_image.textContent = span_text || the_defult_value_image;
            curImageName.value = span_text || the_defult_value_image;
        }
        the_error_of_image = false;
    }else if(the_real_btn_image.files.length > 1){
        let len =the_real_btn_image.files.length;
        span_text = `you can select only one you selected ${len}!`;
        the_span_image.textContent = span_text;
        the_span_image.classList.add("error");
        the_error_of_image = true;
    }else{
        span_text = `this is not a photo this is ${t.type}`;
        the_span_image.textContent = span_text;
        the_span_image.classList.add("error");
        the_error_of_image = true;
    }
});

//video
const the_real_btn_video =  document.querySelector(".input-video");
const the_fake_btn_video = document.querySelector(".btn-video");
const the_span_video = document.querySelector(".text-video");
const curVideoName = document.querySelector(".curVideoName");

let the_error_of_video           //

the_fake_btn_video.addEventListener('click', function(ev){
    the_real_btn_video.click();
    ev.preventDefault();
});;

the_real_btn_video.addEventListener('change',function(){
    let span_text;
    const the_defult_value_video = "No File Chocin";
    let t = the_real_btn_video.files[0];
    let n = 1;
    if(1 == n){//if(t.type == "video/mp4"){
        the_span_video.classList.remove("error");
        for (let i = 0; i < the_real_btn_video.files.length; i++) {
            span_text = the_real_btn_video.files[i].name;
            the_span_video.textContent = span_text || the_defult_value_video;
            curVideoName.value = span_text || the_defult_value_video;
        }
        the_error_of_video = false;
    }else if(the_real_btn_image.files.length > 1){
        let len =the_real_btn_video.files.length;
        span_text = `you can select only one you selected ${len}!`;
        the_span_video.textContent = span_text;
        the_span_video.classList.add("error");
        the_error_of_video = true;
    }else{
        span_text = `this is not a photo this is ${t.type}`;
        the_span_video.textContent = span_text;
        the_span_video.classList.add("error");
        the_error_of_video = true;
    }
});

//same btn the_real_btn_image  
//same btn the_real_btn_video  
const the_title = document.querySelector(".title") ;
const the_des = document.querySelector(".des") ;
//
const the_create_btn = document.querySelector(".the_button") ;

the_create_btn.addEventListener("click",function(ev){

if(the_des.value == "" && 
   the_title.value =="" &&
   the_real_btn_image.files.length == 0 &&
   the_real_btn_video.files.length == 0){

    ev.preventDefault();
    alert("thei is emtey");
    
    
}
});
// form.addEventListener("submit",function(ev){sssssssssssssssssssssssss
// //form
const form = document.querySelector(".form");

form.addEventListener("submit",function(ev){
//     ev.preventDefault();
//     let _fixed_file_object_image;        //
//     let _fixed_file_object_video;
if(the_error_of_video || the_error_of_image){
        ev.preventDefault();//     ev.preventDefault();
    }else{
        
    }
//         // fix file object 1
//         if(the_real_btn_image.files[0] !== undefined){
//         const file_object_image = the_real_btn_image.files[0];
//         const fixed_file_object_image = {
//             'lastModified'     : file_object_image.lastModified,
//             'lastModifiedDate' : file_object_image.lastModifiedDate,
//             'name'             : file_object_image.name,
//             'size'             : file_object_image.size,
//             'type'             : file_object_image.type
//         }
//             _fixed_file_object_image = fixed_file_object_image;
//         }else{        
//             const fixed_file_object_image = {
//                 'lastModified'     : '',
//                 'lastModifiedDate' : '',
//                 'name'             : '',
//                 'size'             : '',
//                 'type'             : ''
//             }
//             _fixed_file_object_image = fixed_file_object_image;
//         }   
//         // fix file object 2
//         if(the_real_btn_video.files[0] !== undefined){
//         const file_object_video = the_real_btn_video.files[0];
//         const fixed_file_object_video = {
//             'lastModified'     : file_object_video.lastModified,
//             'lastModifiedDate' : file_object_video.lastModifiedDate,
//             'name'             : file_object_video.name,
//             'size'             : file_object_video.size,
//             'type'             : file_object_video.type
//         }
//             _fixed_file_object_video = fixed_file_object_video;
//         }else{
//             const fixed_file_object_video = {
//                 'lastModified'     : '',
//                 'lastModifiedDate' : '',
//                 'name'             : '',
//                 'size'             : '',
//                 'type'             : ''
//             }
//             _fixed_file_object_video = fixed_file_object_video;
//         }   
//         //the rest data
//         const FORM_DATA= new FormData(form); 
//         const js_ob = Object.fromEntries(FORM_DATA);
        
//         // FORM_DATA.delete("image");    
//         // FORM_DATA.delete("video");
        
//         // fixed_file_object_image
//         // fixed_file_object_video
//         //the rest data

//         const fullObject = {
//             js_ob,
//             _fixed_file_object_image,
//             _fixed_file_object_video
//         };
//         //encodeing
//     const payload =JSON.stringify(fullObject);
//     console.log(fullObject);




// let file = "";
// fetch('create.php', {  //ress/create_res.php
//     method: 'POST',
//     body: file,
//     headers:{
//         'Content-Type': 'application/json'
//     }
//     })
//     // .then(res2 => res2.json())
//     .then(data => console.log(data))
//     .catch(err => console.log(err))






    
//     fetch('ress/create_res.php', {  //ress/create_res.php
//         method: 'POST',
//         body: payload,
//         headers:{
//             'Content-Type': 'application/json'
//         }
//     })
//     .then(res => res.json())
//     .then(data => console.log(data))
//     .catch(err => console.log(err))
//     
});

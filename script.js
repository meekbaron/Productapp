//getting html element using Dom = document object model
const imageE1 = document.querySelector('.edit-image');
const imageInput = document.querySelector('#image');

//listening for when the user changes the image
imageInput.addEventListener('change', (e)=>{
    //setting the file to a variable
    console.log(e);


    const file = e.target.files[0];//storing the selected file
    const reader = new FileReader();

    //read file as url = uniform resource locator 
    if(file){
        reader.readAsDataURL(file);//reading the file
    }

    reader.onload = ()=>{
        imageE1.src =reader.result;
    };
})

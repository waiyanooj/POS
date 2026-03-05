// Preview Image Before Upload
function previewImg(event){
        let preview = document.getElementById('preview');

        var reader = new FileReader();       
        reader.onload = function(){
            preview.src = reader.result;
        }

        reader.readAsDataURL(event.target.files[0]);
    }



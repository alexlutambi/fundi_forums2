const menuBtn = document.querySelector("#menu-btn");
const closeBtn = document.querySelector("#close-btn");
const menu = document.querySelector(".nav_items");

// open nav menu

menuBtn.addEventListener("click", () => {
    menu.style.display = 'block';
    menuBtn.style.display = 'none';
    closeBtn.style.display = 'inline-block';
})

// close nav menu

closeBtn.addEventListener("click", () => {
    menu.style.display = 'none';
    menuBtn.style.display = 'inline-block';
    closeBtn.style.display = 'none';
})

// show/hide faqs
const faqs = document.querySelectorAll('.faq');

faqs.forEach(faq => {
    faq.addEventListener('click', () => {
        faq.classList.toggle('open');

        //change icon
        const icon = faq.querySelector('.faq_icon i');
        if(icon.className === 'fa fa-plus'){
            icon.className = 'fa fa-minus';
        }else{
            icon.className = 'fa fa-plus'; 
        }

        var open_remove = document.getElementsByClassName("open");
        for(var s = 0; s < open_remove.length; s++){
         var slide_list_id = open_remove[s].id;
        
         if(slide_list_id != faq.id){
            var open_remove_id = document.getElementById(slide_list_id);
            open_remove_id.classList.remove("open");

            const open_remove_icon = open_remove_id.querySelector('.faq_icon i');
            if(open_remove_icon.className === 'fa fa-minus'){
                open_remove_icon.className = 'fa fa-plus';
            }else{
                open_remove_icon.className = 'fa fa-minus'; 
            }
    
         }
       
        }  
    })
})


// add background style to navbar
window.addEventListener('scroll', () => {
    document.querySelector('nav').classList.toggle('window-scroll', window.scrollY > 0);
})
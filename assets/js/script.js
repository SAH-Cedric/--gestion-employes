document.addEventListener("DOMContentLoaded", ()=>{
    const searchInput = document.getElementById("searchInput");
    const filterButtons = document.querySelectorAll(".filter-btn");
    const projectCards = document.querySelectorAll(".project-card");
    function filterProject(){
        const search = searchInput.value.toLowerCase();
        const activeFilter = document.querySelector(".filter-btn.active").getAttribute("data-filter");
        projectCards.forEach(card =>{
        const title =card.querySelector("h6").textContent.toLowerCase();
        const category = card.getAttribute("data-category");

        const enterSearch =title.includes(search)
        const enterCategory = activeFilter === "all" || category === activeFilter;
        if(enterSearch && enterCategory){
            card.style.display = "block";
        } else{
            card.style.display = "none";
        }

        });
    }
    searchInput.addEventListener("input", filterProject);
    filterButtons.forEach(button =>{
        button.addEventListener("click", () =>{
            filterButtons.forEach(btn => btn.classList.remove("active"));
            button.classList.add("active");

            filterProject();
        });
    });
});
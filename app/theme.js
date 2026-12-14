'use strict';

const themeToggle=document.querySelector('[data-theme-toggle]');
const themeStorageKey='terpho-theme';

function applyTheme(theme,persist=false){
    const isDark=theme==='dark';
    document.documentElement.dataset.theme=isDark?'dark':'light';
    if(themeToggle){
        themeToggle.replaceChildren(window.hrIcon(isDark?'sun':'moon'));
        themeToggle.setAttribute('aria-label',isDark?'Switch to light mode':'Switch to dark mode');
        themeToggle.title=isDark?'Switch to light mode':'Switch to dark mode';
        themeToggle.setAttribute('aria-pressed',String(isDark));
    }
    if(persist){
        try{localStorage.setItem(themeStorageKey,isDark?'dark':'light');}
        catch(error){console.warn('Unable to save the theme preference:',error);}
    }
}

applyTheme(document.documentElement.dataset.theme==='dark'?'dark':'light');

if(themeToggle){
    themeToggle.addEventListener('click',()=>{
        applyTheme(document.documentElement.dataset.theme==='dark'?'light':'dark',true);
    });
}

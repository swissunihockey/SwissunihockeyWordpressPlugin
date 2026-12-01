(function () {
    'use strict';
    const root = document.getElementById('swissunihockey-generator');
    if (!root) return;
    const config = JSON.parse(root.dataset.components);
    const select = document.getElementById('swissunihockey-component');
    const fields = document.getElementById('swissunihockey-fields');
    const output = document.getElementById('swissunihockey-output');
    const status = document.getElementById('swissunihockey-copy-status');
    Object.keys(config).forEach(key=>{const option=document.createElement('option');option.value=key;option.textContent=key;select.append(option);});
    select.value='uniho-ranking';
    function update() {
        let result='[swissunihockey component="'+select.value+'"';
        let invalid=false;
        fields.querySelectorAll('input').forEach(input=>{const value=input.value.trim();if (/["\[\]\\\r\n]/.test(value)) invalid=true;else if(value) result+=' '+input.name+'="'+value+'"';});
        output.value=invalid?'':result+']';
        status.textContent=invalid?'Bitte keine Anführungszeichen, Klammern oder Backslashes verwenden.':'';
    }
    function render() {
        fields.replaceChildren();
        config[select.value].forEach(key=>{const p=document.createElement('p'), label=document.createElement('label'), input=document.createElement('input');input.type='text';input.name=key;input.id='swissunihockey-field-'+key;label.htmlFor=input.id;label.textContent=key+' ';if(key==='mode')input.value='by_club';if(key==='season')input.placeholder='Automatisch';input.addEventListener('input',update);p.append(label,input);fields.append(p);});update();
    }
    select.addEventListener('change',render);
    document.getElementById('swissunihockey-copy').addEventListener('click',async()=>{if(!output.value)return;output.select();try{await navigator.clipboard.writeText(output.value);status.textContent='Kopiert.';}catch(e){status.textContent='Bitte mit Ctrl+C kopieren.';}});
    render();
})();

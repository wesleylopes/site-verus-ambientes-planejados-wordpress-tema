(()=>{
 const form=document.querySelector('#verus-project');if(!form)return;
 const list=form.querySelector('#v-photo-list'),ids=form.querySelector('#v-photo-ids'),cover=form.querySelector('#v-cover-id'),preview=form.querySelector('#v-cover-view');
 const sync=()=>{ids.value=[...list.children].map(li=>li.dataset.id).join(',');};
 function photo(data){const img=document.createElement('img');img.src=data.sizes?.medium?.url||data.url;img.alt=data.alt||data.title||'';return img;}
 function add(data){if([...list.children].some(li=>li.dataset.id===String(data.id)))return;
 const li=document.createElement('li');li.dataset.id=data.id;li.append(photo(data));const bar=document.createElement('div');
 for(const [action,label,desc] of [['up','←','Mover foto para antes'],['down','→','Mover foto para depois'],['remove','Remover','Remover foto']]){
 const b=document.createElement('button');b.type='button';b.className=action==='remove'?'button-link-delete':'button';b.dataset.action=action;b.textContent=label;b.setAttribute('aria-label',desc);bar.append(b,document.createTextNode(' '));}
 li.append(bar);list.append(li);}
 form.addEventListener('click',e=>{const b=e.target.closest('[data-action]');if(!b)return;const a=b.dataset.action,li=b.closest('li');
 if(a==='cover'||a==='photos'){const multi=a==='photos',frame=wp.media({title:multi?'Galeria do projeto':'Capa do projeto',library:{type:'image'},multiple:multi?'add':false,button:{text:multi?'Adicionar à galeria':'Usar como capa'}});
 frame.on('select',()=>{const selected=frame.state().get('selection').toJSON();if(multi){selected.forEach(add);sync();}else if(selected[0]){cover.value=selected[0].id;preview.replaceChildren(photo(selected[0]));}});frame.open();return;}
 if(a==='clear-cover'){cover.value='0';preview.replaceChildren();return;}
 if(!li)return;if(a==='up'&&li.previousElementSibling)list.insertBefore(li,li.previousElementSibling);
 if(a==='down'&&li.nextElementSibling)list.insertBefore(li.nextElementSibling,li);
 if(a==='remove')li.remove();sync();
 });
})();

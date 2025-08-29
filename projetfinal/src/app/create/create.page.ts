import { Component, OnInit } from '@angular/core';
import axios from 'axios';

@Component({
  selector: 'app-create',
  templateUrl: './create.page.html',
  styleUrls: ['./create.page.scss'],
})
export class CreatePage implements OnInit {
  
formData= {
  
  Nom :"",
  Montant:"",
  Description:"",
  Frequence:""

}


  constructor() { }

  ngOnInit() {
  }
  create(){
    console.log(this.formData);
   axios.post("http://localhost/revenu.php",this.formData)
   .then(
    
    (response) =>{
      console.log(response);
  })
    .catch((error)=>{
      console.log(error);
    })
  
    
  }

}

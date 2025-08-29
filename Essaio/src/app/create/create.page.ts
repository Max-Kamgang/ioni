import { Component, OnInit } from '@angular/core';

@Component({
  selector: 'app-create',
  templateUrl: './create.page.html',
  styleUrls: ['./create.page.scss'],
})
export class CreatePage implements OnInit {
  Nom : string ='';
  Montant : string ='';
  Description : string ='';
  Frequence: String ='';
 
 

  constructor() { }

  ngOnInit() {
  }
  create(){ 
    console.log('Create');
    console.log(this.Nom);
    console.log(this.Montant);
    console.log(this.);


  }

}

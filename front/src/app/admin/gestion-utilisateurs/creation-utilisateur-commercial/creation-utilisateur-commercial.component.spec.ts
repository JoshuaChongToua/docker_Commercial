import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CreationUtilisateurCommercialComponent } from './creation-utilisateur-commercial.component';

describe('CreationUtilisateurCommercialComponent', () => {
  let component: CreationUtilisateurCommercialComponent;
  let fixture: ComponentFixture<CreationUtilisateurCommercialComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CreationUtilisateurCommercialComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(CreationUtilisateurCommercialComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

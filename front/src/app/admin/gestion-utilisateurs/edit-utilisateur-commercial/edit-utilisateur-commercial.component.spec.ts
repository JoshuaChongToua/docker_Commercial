import { ComponentFixture, TestBed } from '@angular/core/testing';

import { EditUtilisateurCommercialComponent } from './edit-utilisateur-commercial.component';

describe('EditUtilisateurCommercialComponent', () => {
  let component: EditUtilisateurCommercialComponent;
  let fixture: ComponentFixture<EditUtilisateurCommercialComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [EditUtilisateurCommercialComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(EditUtilisateurCommercialComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

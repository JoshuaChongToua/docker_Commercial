import { ComponentFixture, TestBed } from '@angular/core/testing';

import { EditEtatProspectComponent } from './edit-etat-prospect.component';

describe('EditEtatProspectComponent', () => {
  let component: EditEtatProspectComponent;
  let fixture: ComponentFixture<EditEtatProspectComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [EditEtatProspectComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(EditEtatProspectComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

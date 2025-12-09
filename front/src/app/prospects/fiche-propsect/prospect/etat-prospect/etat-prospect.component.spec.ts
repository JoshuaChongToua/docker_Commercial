import { ComponentFixture, TestBed } from '@angular/core/testing';

import { EtatProspectComponent } from './etat-prospect.component';

describe('EtatProspectComponent', () => {
  let component: EtatProspectComponent;
  let fixture: ComponentFixture<EtatProspectComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [EtatProspectComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(EtatProspectComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

import { ComponentFixture, TestBed } from '@angular/core/testing';

import { HistoEtatProspectComponent } from './histo-etat-prospect.component';

describe('HistoEtatProspectComponent', () => {
  let component: HistoEtatProspectComponent;
  let fixture: ComponentFixture<HistoEtatProspectComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [HistoEtatProspectComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(HistoEtatProspectComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

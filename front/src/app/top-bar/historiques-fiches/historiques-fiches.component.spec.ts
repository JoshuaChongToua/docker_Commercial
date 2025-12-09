import { ComponentFixture, TestBed } from '@angular/core/testing';

import { HistoriquesFichesComponent } from './historiques-fiches.component';

describe('HistoriquesFichesComponent', () => {
  let component: HistoriquesFichesComponent;
  let fixture: ComponentFixture<HistoriquesFichesComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [HistoriquesFichesComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(HistoriquesFichesComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

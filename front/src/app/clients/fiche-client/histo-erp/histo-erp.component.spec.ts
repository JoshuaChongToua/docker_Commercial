import { ComponentFixture, TestBed } from '@angular/core/testing';

import { HistoErpComponent } from './histo-erp.component';

describe('HistoErpComponent', () => {
  let component: HistoErpComponent;
  let fixture: ComponentFixture<HistoErpComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [HistoErpComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(HistoErpComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

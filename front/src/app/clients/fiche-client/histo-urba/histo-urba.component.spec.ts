import { ComponentFixture, TestBed } from '@angular/core/testing';

import { HistoUrbaComponent } from './histo-urba.component';

describe('HistoUrbaComponent', () => {
  let component: HistoUrbaComponent;
  let fixture: ComponentFixture<HistoUrbaComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [HistoUrbaComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(HistoUrbaComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

import { ComponentFixture, TestBed } from '@angular/core/testing';

import { HistoLogsComponent } from './histo-logs.component';

describe('HistoLogsComponent', () => {
  let component: HistoLogsComponent;
  let fixture: ComponentFixture<HistoLogsComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [HistoLogsComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(HistoLogsComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

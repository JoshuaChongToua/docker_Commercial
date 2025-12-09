import { ComponentFixture, TestBed } from '@angular/core/testing';

import { ReportAlerteComponent } from './report-alerte.component';

describe('ReportAlerteComponent', () => {
  let component: ReportAlerteComponent;
  let fixture: ComponentFixture<ReportAlerteComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [ReportAlerteComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(ReportAlerteComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

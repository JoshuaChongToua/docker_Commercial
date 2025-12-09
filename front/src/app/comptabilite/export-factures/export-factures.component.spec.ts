import { ComponentFixture, TestBed } from '@angular/core/testing';

import { ExportFacturesComponent } from './export-factures.component';

describe('ExportFacturesComponent', () => {
  let component: ExportFacturesComponent;
  let fixture: ComponentFixture<ExportFacturesComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [ExportFacturesComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(ExportFacturesComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

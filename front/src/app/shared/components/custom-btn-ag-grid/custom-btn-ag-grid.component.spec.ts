import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CustomBtnAgGridComponent } from './custom-btn-ag-grid.component';

describe('CustomBtnAgGridComponent', () => {
  let component: CustomBtnAgGridComponent;
  let fixture: ComponentFixture<CustomBtnAgGridComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CustomBtnAgGridComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(CustomBtnAgGridComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CustomBtnActionUrbaAgGridComponent } from './custom-btn-action-urba-ag-grid.component';

describe('CustomBtnActionUrbaAgGridComponent', () => {
  let component: CustomBtnActionUrbaAgGridComponent;
  let fixture: ComponentFixture<CustomBtnActionUrbaAgGridComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CustomBtnActionUrbaAgGridComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(CustomBtnActionUrbaAgGridComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

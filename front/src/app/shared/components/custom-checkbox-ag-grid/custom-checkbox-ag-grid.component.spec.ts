import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CustomCheckboxAgGridComponent } from './custom-checkbox-ag-grid.component';

describe('CustomCheckboxAgGridComponent', () => {
  let component: CustomCheckboxAgGridComponent;
  let fixture: ComponentFixture<CustomCheckboxAgGridComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CustomCheckboxAgGridComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(CustomCheckboxAgGridComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

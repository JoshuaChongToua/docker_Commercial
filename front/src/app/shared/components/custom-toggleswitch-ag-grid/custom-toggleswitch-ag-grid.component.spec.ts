import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CustomToggleswitchAgGridComponent } from './custom-toggleswitch-ag-grid.component';

describe('CustomToggleswitchAgGridComponent', () => {
  let component: CustomToggleswitchAgGridComponent;
  let fixture: ComponentFixture<CustomToggleswitchAgGridComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CustomToggleswitchAgGridComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(CustomToggleswitchAgGridComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

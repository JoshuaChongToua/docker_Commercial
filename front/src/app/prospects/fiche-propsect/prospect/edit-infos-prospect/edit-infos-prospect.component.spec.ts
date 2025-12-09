import { ComponentFixture, TestBed } from '@angular/core/testing';

import { EditInfosProspectComponent } from './edit-infos-prospect.component';

describe('EditInfosProspectComponent', () => {
  let component: EditInfosProspectComponent;
  let fixture: ComponentFixture<EditInfosProspectComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [EditInfosProspectComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(EditInfosProspectComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
